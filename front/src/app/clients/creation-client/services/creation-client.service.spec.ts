import { TestBed } from '@angular/core/testing';

import { CreationClientService } from './creation-client.service';

describe('CreationClientService', () => {
  let service: CreationClientService;

  beforeEach(() => {
    TestBed.configureTestingModule({});
    service = TestBed.inject(CreationClientService);
  });

  it('should be created', () => {
    expect(service).toBeTruthy();
  });
});
