import { TestBed } from '@angular/core/testing';

import { InfosProspectService } from './infos-prospect.service';

describe('InfosProspectService', () => {
  let service: InfosProspectService;

  beforeEach(() => {
    TestBed.configureTestingModule({});
    service = TestBed.inject(InfosProspectService);
  });

  it('should be created', () => {
    expect(service).toBeTruthy();
  });
});
