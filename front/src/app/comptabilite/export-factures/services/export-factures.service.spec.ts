import { TestBed } from '@angular/core/testing';

import { ExportFacturesService } from './export-factures.service';

describe('ExportFacturesService', () => {
  let service: ExportFacturesService;

  beforeEach(() => {
    TestBed.configureTestingModule({});
    service = TestBed.inject(ExportFacturesService);
  });

  it('should be created', () => {
    expect(service).toBeTruthy();
  });
});
