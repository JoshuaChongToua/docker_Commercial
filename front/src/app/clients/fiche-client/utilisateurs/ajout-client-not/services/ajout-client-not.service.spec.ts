import { TestBed } from '@angular/core/testing';

import { AjoutClientNotService } from './ajout-client-not.service';

describe('AjoutClientNotService', () => {
  let service: AjoutClientNotService;

  beforeEach(() => {
    TestBed.configureTestingModule({});
    service = TestBed.inject(AjoutClientNotService);
  });

  it('should be created', () => {
    expect(service).toBeTruthy();
  });
});
